async function testAjax() {
    try {
        const result = await CNBSAjax.get(
            "/community-notice-board/search.php?ajax=1");

        console.log("AJAX working:", result);

    } catch (error) {
        console.error("AJAX failed:", error);
    }
}

testAjax();